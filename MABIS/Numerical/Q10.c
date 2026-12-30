#include <stdio.h>
#include <conio.h>
int main()
{
    int n, i;
    float x[20], y[20], h, first, second;
    printf("Enter the number of data points: \n");
    scanf("%d", &n);
    printf("Enter the values of x & y:\n");
    for(i=0; i<n; i++)
        scanf("%f%f", &x[i], &y[i]);
    h = x[1] - x[0];
    printf("\n x \t First Derivative \t Second Derivative \n");
    for(i=1; i<n-1; i++)
    {
        first = (y[i+1] - y[i-1]) / (2 * h);
        second = (y[i+1] - 2 * y[i] + y[i-1]) / (h * h);
        printf("%*.2f \t\t .4f \t\t .4f \n", x[i], first, second);
    }
    return 0;
}

