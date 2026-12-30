#include <stdio.h>
#include <conio.h>

float f(float x, float y)
{
    return x / y;
}

int main()
{
    int i, n;
    float x, y, h, xn;
    
    printf("Enter initial values of x & y: ");
    scanf("%f %f", &x, &y);
    
    printf("Enter the value of x to find y: ");
    scanf("%f", &xn);
    
    printf("Enter step size: ");
    scanf("%f", &h);
    
    n = (int)((xn - x) / h);
    
    for (i = 1; i <= n; i++)
    {
        y = y + h * f(x, y);
        x = x + h;
    }
    
    printf("Value of y at x = %.4f is %.4f\n", xn, y);
    
    getch();
    return 0;
}

