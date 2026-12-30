#include <stdio.h>
#include <conio.h>
#include <math.h>

int main() {
    int n, i;
    float x[20], y[20], Y;
    float sx = 0, sy = 0, sxy = 0, sx2 = 0;
    float a, b, A;

    printf("Enter the number of data points: ");
    scanf("%d", &n);

    printf("Enter the values of x & y:\n");
    for(i = 0; i < n; i++) {
        scanf("%f %f", &x[i], &y[i]);
        
        // Linear transformation for exponential curve fitting
        Y = log(y[i]); 
        
        // Sum calculations
        sx = sx + x[i];
        sy = sy + Y;
        sxy = sxy + x[i] * Y;
        sx2 = sx2 + x[i] * x[i];
    }

    // Calculating least squares parameters
    b = (n * sxy - sx * sy) / (n * sx2 - sx * sx);
    A = (sy - b * sx) / n;
    a = exp(A);

    // Displaying the fitted equation
    printf("Fitted equation is: y = %.4f * e^(%.4fx)\n", a, b);

    return 0;
}

